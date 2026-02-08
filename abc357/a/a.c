#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,m;
  int t;
  int cnt = 0;
  scanf("%d %d",&n,&m);
  for (int i = 0; i <n; i++) {
	scanf("%d",&t);
	m -= t;
	if (m >= 0)
		cnt++;
  }
  printf("%d\n",cnt);
  return 0;
}
