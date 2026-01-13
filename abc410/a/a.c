#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,k;
  int cnt = 0;
  int a[104] = {0};
  scanf("%d",&n);
  for (int i = 0; i < n; i++) {
	scanf("%d",&a[i]);
  }
  scanf("%d", &k);
  for (int i = 0; i < n; i++) {
	if (a[i] >= k) {
		cnt++;
	}
  }
  printf("%d\n", cnt);
  return 0;
}
