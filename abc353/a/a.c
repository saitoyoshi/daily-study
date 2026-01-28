#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,t,i;
  int first;
  scanf("%d", &n);
  if (n == 1) {
	puts("-1");
	return 0;
  }
  scanf("%d",&first);
  for (i = 2; i <= n; i++) {
	scanf("%d",&t);
	if (first < t) {
		printf("%d\n", i);
		return 0;
	}
  }
  printf("%d\n",-1);
  return 0;
}
