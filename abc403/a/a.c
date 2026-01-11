#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n;
  int t;
  int r = 0;
  scanf("%d",&n);
  for (int i = 0; i < n; i++) {
	scanf("%d",&t);
	if (i % 2 == 0) {
		r += t;
	}
  }
  printf("%d\n",r);
  return 0;
}
